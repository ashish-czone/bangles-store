import React, { Component } from 'react';
import { Container, Content, Text, Card, Header, Body, Button, Title, CardItem, H2, Left, Icon, Right, Footer, FooterTab, Badge } from 'native-base';
import { fetchProductDetail } from '../Actions/index.js';
import {bindActionCreators} from 'redux';
import {connect} from 'react-redux';
import {Image, ScrollView, StyleSheet, View} from 'react-native'
import PropTypes from 'prop-types'
import Swiper from 'react-native-swiper';

const styles = StyleSheet.create({
    wrapper: {
        height: 300
    },
    slide: {
        flex: 1,
        justifyContent: 'center',
        alignItems: 'center'
    },
})


class ProductScreen extends Component{

    componentDidMount(){
        this.props.fetchProductDetail(this.props.navigation.getParam('id'));
    }

    render(){
        let images = [];
        _.each(this.props.product.images, (image) => {
            images.push({
                source: {uri: image.file_thumbnails.THUMB_IMAGE_GALLERY_BIG}
            })
        });

        return(
            <Container>


                <Header>
                    <Left>
                        <Button transparent onPress={this.props.navigation.openDrawer}>
                            <Icon name='menu' />
                        </Button>
                    </Left>
                    <Body>
                    <Title>Product</Title>
                    </Body>
                    <Right>
                        <Button transparent onPress={this.props.navigation.openDrawer}>
                            <Icon name='cart' />
                            <Badge>
                                <Text>2</Text>
                            </Badge>
                        </Button>
                    </Right>
                </Header>
                <Content>
                    <H2>{this.props.product.title}</H2>
                    {this.props.product.images &&
                        <Swiper style={styles.wrapper} showsButtons={true}>
                            {this.props.product.images.map(function (image, index) {
                                return <View style={styles.slide} key={index}>
                                    <Image source={{uri:image.file_thumbnails.THUMB_IMAGE_GALLERY_BIG}}
                                           style={{width: 300, height: 300}}
                                    />
                                </View>

                            })}

                        </Swiper>
                    }

                </Content>
                <Footer>
                    <FooterTab>
                        <Button full>
                            <Text>Cart</Text>
                        </Button>
                    </FooterTab>
                    <FooterTab>
                        <Button full>
                            <Text>Wishlist</Text>
                        </Button>
                    </FooterTab>
                </Footer>
            </Container>

        );
    }
}


function mapStateToProps(state, props){
    let id = props.navigation.getParam('id');
    let product = _.find(state.products,  (product) => {
        return parseInt(product.id) === parseInt(id);
    });
    return{
        product : product || {}
    };
}

function matchDispatchToProps(dispatch, props){
    return bindActionCreators({fetchProductDetail: fetchProductDetail}, dispatch)
}

export default connect(mapStateToProps, matchDispatchToProps)(ProductScreen);
